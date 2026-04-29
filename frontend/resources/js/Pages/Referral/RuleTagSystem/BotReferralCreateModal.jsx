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

export function BotReferralCreateModal({
                                           showForm,
                                           closeAction,
                                           createAction,
                                           tags
                                       }) {
    const [numberReferrals, setNumberReferrals] = useState(null)
    const [balance, setBalance] = useState(null)
    const [tag, setTag] = useState(null)

    return <Modal show={showForm} onHide={closeAction}>
        <Modal.Header closeButton>
            <Modal.Title>Добавить</Modal.Title>
        </Modal.Header>
        <Modal.Body>
            <FormGroup>
                <label htmlFor="name">Пригласив</label>
                <input type="number" id="rewardLevel" value={numberReferrals}
                       onChange={(e) => setNumberReferrals(e.target.value)}
                />
            </FormGroup>
            <FormGroup>
                <label htmlFor="name">Баланс</label>
                <input type="number" id="rewardLevel" value={balance}
                       onChange={(e) => setBalance(e.target.value)}
                />
            </FormGroup>
            <FormGroup>
                <label htmlFor="tagSelect">Установить тег</label>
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
            <Button variant="primary" onClick={() => createAction(tag, numberReferrals, balance)}>
                Добавить
            </Button>
        </Modal.Footer>
    </Modal>;
}