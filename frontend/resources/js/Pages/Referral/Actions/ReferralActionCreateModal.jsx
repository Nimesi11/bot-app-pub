import {useState} from "react";
import Modal from "react-bootstrap/Modal";
import {Button} from "react-bootstrap";
import styled from "styled-components";

const FormGroup = styled.div.attrs({
    className: 'form-group'
})`
    margin-bottom: 6px;
`
const Select = styled.select.attrs({as: 'select'})``

export function ReferralActionCreateModal({
                                           showForm,
                                           closeAction,
                                           createAction,
                                           tags
                                       }) {

    const [name, setName] = useState('')
    const [tag, setTag] = useState(null)

    return <Modal show={showForm} onHide={closeAction}>
        <Modal.Header closeButton>
            <Modal.Title>Добавить</Modal.Title>
        </Modal.Header>
        <Modal.Body>
            <FormGroup>
                <label htmlFor="name">Событие</label>
                <input type="text" id="rewardLevel" value={name}
                       onChange={(e) => setName(e.target.value)}
                />
            </FormGroup>
            <FormGroup>
                <label htmlFor="tagSelect">Если есть тег, считать выполненым (необзязательно )</label>
                <Select
                    className="form-control"
                    id="tagSelect"
                    value={tag}
                    onChange={(e) => setTag(parseInt(e.target.value, 10))}
                >
                    {tags.map((item) => (
                        <option key={item.id} value={item.id}>
                            {item.name}
                        </option>
                    ))}
                </Select>
            </FormGroup>
        </Modal.Body>
        <Modal.Footer>
            <Button variant="secondary" onClick={closeAction}>
                Закрыть
            </Button>
            <Button variant="primary" onClick={() => createAction(name, tag)}>
                Добавить
            </Button>
        </Modal.Footer>
    </Modal>;
}