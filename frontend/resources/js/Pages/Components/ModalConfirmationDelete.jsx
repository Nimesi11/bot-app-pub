import Modal from "react-bootstrap/Modal";
import {Button, FormGroup} from "react-bootstrap";
import styled from "styled-components";

const ParentContainer = styled.div`
  display: flex;
  justify-content: center;
  align-items: center;
`
const ButtonContainer = styled.div`
  margin: 10px;
  display: inline;
`

export function ModalConfirmationDelete({ showModal, closeModal, confirmationDelete }) {
    return <>
        <Modal show={showModal} onHide={closeModal} >
            <Modal.Header closeButton>
                <Modal.Title>Выполнить удаление?</Modal.Title>
            </Modal.Header>
            <Modal.Body>
                <FormGroup>
                    <ParentContainer>
                        <ButtonContainer>
                            <Button variant="primary" onClick={confirmationDelete}>Да</Button>
                        </ButtonContainer>
                        <ButtonContainer>
                            <Button variant="secondary" onClick={closeModal}>Нет</Button>
                        </ButtonContainer>
                    </ParentContainer>
                </FormGroup>
            </Modal.Body>
        </Modal>
    </>;
}