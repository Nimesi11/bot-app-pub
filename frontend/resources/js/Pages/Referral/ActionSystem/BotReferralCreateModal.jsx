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
                                           steps,
                                           actions,
                                           tags,
                                           buttons
                                       }) {

    const [action, setAction] = useState(null)
    const [notification, setNotification] = useState(null)
    const [tag, setTag] = useState(null)
    const [button, setButton] = useState(null)

    return <Modal show={showForm} onHide={closeAction}>
        <Modal.Header closeButton>
            <Modal.Title>Добавить</Modal.Title>
        </Modal.Header>
        <Modal.Body>
            <FormGroup>
                <label htmlFor="name">Событие</label>
                <Select className={'form-control'}
                        onChange={(e) => setAction(parseInt(e.target.value, 10))}>
                    <option key={-1} value={null}></option>
                    {
                        actions.map((item, index) => {
                            if (item.id === action) {
                                return <option key={item.id} value={item.id} selected={true}>{item.name}</option>
                            } else {
                                return <option key={item.id} value={item.id}>{item.name}</option>
                            }
                        })
                    }
                </Select>
            </FormGroup>
            <FormGroup>
                <label htmlFor="name">Уведомление</label>
                <Select className={'form-control'}
                        onChange={(e) => setNotification(parseInt(e.target.value, 10))}>
                    <option key={-1} value={null}></option>
                    {
                        steps.map((item, index) => {
                            if (item.id === notification) {
                                return <option key={item.id} value={item.id} selected={true}>{item.name}</option>
                            } else {
                                return <option key={item.id} value={item.id}>{item.name}</option>
                            }
                        })
                    }
                </Select>
            </FormGroup>
            <FormGroup>
                <label htmlFor="name">Установить тег</label>
                <Select className={'form-control'}
                        onChange={(e) => setTag(parseInt(e.target.value, 10))}>
                    <option key={-1} value={null}></option>
                    {
                        tags.map((item, index) => {
                            if (item.id === tag) {
                                return <option key={item.id} value={item.id} selected={true}>{item.name}</option>
                            } else {
                                return <option key={item.id} value={item.id}>{item.name}</option>
                            }
                        })
                    }
                </Select>
            </FormGroup>
            <FormGroup>
                <label htmlFor="name">Проверить событие по кнопке (только подписка)</label>
                <Select className={'form-control'}
                        onChange={(e) => setButton(parseInt(e.target.value, 10))}>
                    <option key={-1} value={null}></option>
                    {
                        buttons.map((item, index) => {
                            if (item.buttonId === button) {
                                return <option key={item.buttonId} value={item.buttonId}
                                               selected={true}>{item.title}</option>
                            } else {
                                return <option key={item.buttonId} value={item.buttonId}>{item.title}</option>
                            }
                        })
                    }
                </Select>
            </FormGroup>
        </Modal.Body>
        <Modal.Footer>
            <Button variant="secondary" onClick={closeAction}>
                Закрыть
            </Button>
            <Button variant="primary" onClick={() => createAction(
                action,
                notification,
                tag,
                button,
            )}>
                Добавить
            </Button>
        </Modal.Footer>
    </Modal>;
}